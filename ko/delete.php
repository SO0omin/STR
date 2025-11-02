<?php
    session_start();
    $mysqli = new mysqli('localhost', 'root', '', 'train_database');
    if ($mysqli->connect_error) {
        die("Connection failed: " . $mysqli->connect_error);
    }
    
    $mysqli->set_charset('utf8');
    
    $username = $_SESSION['username'];
    
    if(isset($username)&&isset($_POST['del_username'])){ //회원탈퇴하기
        $del_username = $_POST['del_username'];
        $stmt = $mysqli->prepare("DELETE FROM users WHERE username = ?");
        $stmt->bind_param('s',$del_username);

        if($stmt->execute()){
            session_unset();
            session_destroy();
            header("Location: login.php");
            exit();
        }
    }

    if(isset($_POST['del_order'])){ //예약삭제하기
        $del_order = $_POST['del_order'];
        $total_person = $_POST['total_person'];
        $train_id = $_POST['train_id'];
        $seats = substr($_POST['seats'],0,2); 
        if($seats === "A1"){
            $last_seat_number = null;
        } else {
            if(in_array($seats[1],[2,3,4])){
                $last_seat_number = $seats[0] .((int)$seats-1);
            } else {
                $last_seat_number = chr(ord($seats[0])-1) .'4';
            }
        }
        //좌석 취소
        $stmt = $mysqli->prepare("UPDATE train_schedule SET rest_seat = rest_seat + ?, last_seat_number = ? WHERE train_id = ?");
        $stmt->bind_param('isi',$total_person, $last_seat_number, $train_id);
        $stmt->execute();

        $stmt = $mysqli->prepare("DELETE FROM reservations WHERE order_id = ?");
        $stmt->bind_param('s',$del_order);
        $stmt->execute();
    
        if(isset($username)){
            header("Location: myPage.php");
            exit();
        } else header("Location: index.php");
    }
?>