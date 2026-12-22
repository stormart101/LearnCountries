<?php
	session_start();
	require_once('dbconfig/config.php');

    // Generate CSRF token if it doesn't exist
    if (!isset($_SESSION['csrf_token'])) {
         $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
?>

<!DOCTYPE html>
<html>
<head>
<title>Login Page</title>
<link rel="stylesheet"  type="text/css" href="login-register-style.css">
<script>
        function validateForm() {
            var inputValue = document.getElementById('inputField').value;
            var regex = /^[a-zA-Z0-9 _- ]+$/; // Allow only letters, numbers, and spaces
            
            if (!regex.test(inputValue)) {
                alert("потребителското име съдържа невалидни символи.");
                return false; // Prevent form submission
            }
            return true; // Proceed with form submission
        }
    </script>
</head>
<body>
<img src="Blank_World_Map_2022.png" alt = "slow PC" class = "dragme">
	<div id="main-wrapper">
	<center><h2>Вход</h2></center>
		<form action="login.php" method="post" onsubmit="return validateForm()">
		
			<div class="inner_container">

                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

				<label><b>Потребителско име:</b></label>
				<input id = "inputField" type="text" placeholder="" name="username" required>
				<label><b>Парола:</b></label>
				<input type="password" placeholder="" name="password" required>
                <a href="changePassword.php">Забравена парола!</a>
				<button class="login_button" name="login" type="submit">Вход</button>
				<a href="register.php"><button type="button" class="register_btn">Регистрация</button></a>
                <a href="index.html"><button type="button" class="back_btn_login"><< Назад</button></a>
			</div>
		</form>
		
<?php



    if(isset($_POST['login'])) {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            // CSRF token validation failed
            exit("CSRF token validation failed.");
        }

        @$username = $_POST['username'];
        @$password = $_POST['password'];

        // Подготовка на заявката с параметризирани стойности
        $query = "SELECT * FROM users WHERE username=? AND password=?";
        
        // Подготовка на заявката
        $stmt = mysqli_prepare($con, $query);
        
        // Проверка за грешки при подготовката на заявката
        if ($stmt) {
			$hashPassword = md5($password);
            // Свързване на параметрите със стойности
            mysqli_stmt_bind_param($stmt, "ss", $username, $hashPassword);
            
            // Изпълнение на заявката
            mysqli_stmt_execute($stmt);
            
            // промяна на id
            session_regenerate_id(true);

            // Получаване на резултата
            $query_run = mysqli_stmt_get_result($stmt);
            
            // Проверка за наличие на резултати
            if(mysqli_num_rows($query_run) > 0) {
                // Ако има резултати, влизаме в системата
                $row = mysqli_fetch_array($query_run, MYSQLI_ASSOC);
                $_SESSION['username'] = $username;
                $_SESSION['password'] = $password;
             //   echo '<script type="text/javascript">alert("успешно влизане делете дис месаге")</script>';
                header( "Location: quizz.php");
            }
			else {
                // Ако няма резултати, извеждаме съобщение за грешка
                echo '<script type="text/javascript">alert("грешно потребителско име или парола")</script>';
            }
        } else {
            // Ако има грешка при подготовката на заявката, извеждаме съобщение за грешка
            echo '<script type="text/javascript">alert("Database Error")</script>';
        }

        // Затваряне на връзката към базата данни
        mysqli_stmt_close($stmt);
    	}
?>
</body>
</html>