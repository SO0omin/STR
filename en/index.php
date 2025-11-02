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

        /* 로그인 버튼을 오른쪽으로 밀기 */
        #left {
            margin-left: auto; /* 로그인 버튼을 오른쪽 끝으로 밀어내기 */
        }
        .checking-container {
            width: 100%;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);

        }
        input, select {
            width: 200px;
            font-size: 14px;
            border: 1px solid white;
            border-radius: 4px;
            padding: 10px;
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
        button {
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
        tr{
            width:100%;
        }
        th{
            width: 300px;
            padding: 10px;
        }
        #close-popup{
            max-width: 100px;
            height: 40px;
            padding:10px;
            margin-bottom: 5px;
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
        <form action="trainRetrieve.php" method="GET" onsubmit="return validateForm()">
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
                    echo '<option value="'.$row['station_id'].'">'.$row['station_name'].'</option>';
                }
                ?>
            </select></td>
            <th><label for="arrival">Arrival Station</label>&nbsp &nbsp &nbsp</th>
            <td><select id="arrival" name="arrival">
                <?php
                $sql_arrival = "SELECT station_id, station_name FROM stations";
                $result_arrival = $conn->query($sql_arrival);
                
                while($row = $result_arrival->fetch_assoc()) {
                    echo '<option value="'.$row['station_id'].'">'.$row['station_name'].'</option>';
                }
                
                ?>
            </select></td></tr><br>
            <tr>
                <th><label for="departmentDay">Depature Date</label>&nbsp &nbsp &nbsp</th>
                <td><input type="date" id="departmentDay" name="departmentDay"></td>

                <th><label for="total" class="open-popup-label">Number of people</label></th><td  class="open-popup-label">Total <span id="total">1</span></td> 
                <div class="popup-container" id="popup" style="display: none;">
                    <p style="display: flex; justify-content: space-between; align-items: center;">Select Passengers <button type="button" id="close-popup">Close</button></p><hr>
                    Adult(13 and above)&nbsp&nbsp &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<div class="custom-number">
                        <button type="button" class="btn-decrease">-</button>
                        <input type="number" class="count-input" id="adult" name="person[adult]" value="1" min="0">
                        <button type="button" class="btn-increase">+</button>
                    </div><br>
                    Child(6 to 12)&nbsp &nbsp &nbsp&nbsp &nbsp &nbsp&nbsp &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp &nbsp &nbsp&nbsp &nbsp &nbsp&nbsp&nbsp<div class="custom-number">
                        <button type="button" class="btn-decrease">-</button>
                        <input type="number" class="count-input" id="child" name="person[child]" value="0" min="0">
                        <button type="button" class="btn-increase">+</button>
                    </div><br>
                    Infant(Under 6 years old)&nbsp &nbsp &nbsp<div class="custom-number">
                        <button type="button" class="btn-decrease">-</button>
                        <input type="number" class="count-input"  id="infant" name="person[infant]" value="0" min="0">
                        <button type="button" class="btn-increase">+</button>
                    </div><br>
                    Elderly(65 and above)&nbsp &nbsp &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<div class="custom-number">
                        <button type="button" class="btn-decrease">-</button>
                        <input type="number" class="count-input" id="elderly" name="person[elderly]" value="0" min="0">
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
        function changeLanguage(lang) {
            if(lang) {
                const currentFile = "<?php echo basename($_SERVER['PHP_SELF']); ?>";
                window.location.href = '/STR/' + lang + '/' + currentFile;
            }
        }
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