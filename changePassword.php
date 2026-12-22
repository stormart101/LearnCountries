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
<title>Sign Up Page</title>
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
	<center><h2>Промяна на парола</h2></center>
		<form action="changePassword.php" method="post" onsubmit="return validateForm()">
			<div class="inner_container">

                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
			
                <label><b>Потребителско име:</b></label>
				<input id = "inputField" type="text" placeholder="" name="username" maxlength="20" required>

                <label><b>имейл:</b></label>
				<input type="email" placeholder=""  name="email" oninvalid="this.setCustomValidity('Моля, въведете валиден имейл адрес!')" oninput="this.setCustomValidity('')" required>

				<label><b>нова парола:</b></label>
				<input type="password" placeholder="" name="password" required>

				<label><b>потвърди новата парола:</b></label>
				<input type="password" placeholder="" name="cpassword" required>
                
               
				
                <button name="register" class="sign_up_btn" type="submit">изпрати</button>

				<a href="login.php"><button type="button" class="back_btn"><< Назад</button></a>
			</div>
		</form>
		
<?php
    if(isset($_POST['register'])) {

        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            // CSRF token validation failed
            exit("CSRF token validation failed.");
        }

        @$username = $_POST['username'];
        @$password = $_POST['password'];
        @$cpassword = $_POST['cpassword'];
        @$email = $_POST['email'];
        
        // Проверка дали паролите съвпадат
        if($password == $cpassword) {
            // Подготовка на заявката за проверка на наличие на потребител със същото потребителско име
            $query = "SELECT * FROM users WHERE username=?";
            $queryEmail = "SELECT * FROM users WHERE email=?";
            // Подготовка на заявката
            $stmt = mysqli_prepare($con, $query);
            $stmtEmail = mysqli_prepare($con, $queryEmail);
            // Проверка за грешки при подготовката на заявката
            if ($stmt && $stmtEmail) {
                // Свързване на параметър със стойност
                mysqli_stmt_bind_param($stmt, "s", $username);
                mysqli_stmt_bind_param($stmtEmail, "s", $email);
                // Изпълнение на заявката
                mysqli_stmt_execute($stmt);
                // Получаване на резултата
                $query_run = mysqli_stmt_get_result($stmt);
                 // Изпълнение на заявката
                mysqli_stmt_execute($stmtEmail);
                // Получаване на резултата
                $query_runEmail = mysqli_stmt_get_result($stmtEmail);
                // Проверка за наличие на потребител със същото потребителско име
                if(mysqli_num_rows($query_run) == 0) {
                    echo '<script type="text/javascript">alert("Няма такова потребителско име!")</script>';
                }
                elseif(mysqli_num_rows($query_runEmail) == 0){
                    echo '<script type="text/javascript">alert("Няма такъв имейл!")</script>';
                }
                else {
                    // Подготовка на заявката за добавяне на нов потребител
                    $query = "UPDATE users SET password = ? WHERE username = ?";
                    
                    // Подготовка на заявката
                    $stmt = mysqli_prepare($con, $query);
                    
                    // Проверка за грешки при подготовката на заявката
                    if ($stmt) {
                        // Свързване на параметрите със стойности
						$hashPassword = md5($password);
                        mysqli_stmt_bind_param($stmt, "ss", $hashPassword, $username);
                        
                        // Изпълнение на заявката
                        mysqli_stmt_execute($stmt);
                        
                        // Проверка за грешки при изпълнението на заявката
                    if (mysqli_stmt_affected_rows($stmt) > 0) {
                        // Извеждане на съобщение за успешна регистрация
                        echo '<script type="text/javascript">alert("успешна промяна на парола!")</script>';
    
                        // промяна на id
                        session_regenerate_id(true);

                        // Сесията се запазва само ако всичко е преминало успешно
                        $_SESSION['username'] = $username;
                        $_SESSION['password'] = $password;
                        
                     //   header( "Location: login.php");
                     echo   '<script type="text/javascript">
                                window.location.href = "login.php";
                            </script>';
                    }   
                    } else {
                        // Ако има грешка при подготовката на заявката, извеждаме съобщение за грешка
                        echo '<p class="bg-danger msg-block">Промяната на паролата е неуспешна поради грешка в сървъра. Моля опитайте по-късно!</p>';
                    }
                }
            } else {
                // Ако има грешка при подготовката на заявката, извеждаме съобщение за грешка
                echo '<script type="text/javascript">alert("DB error")</script>';
            }

            // Затваряне на връзката към базата данни
            mysqli_stmt_close($stmt);
            mysqli_close($con);
        } else {
            // Ако паролите не съвпадат, извеждаме съобщение за грешка
            echo '<script type="text/javascript">alert("паролите не съвпадът.")</script>';
        }
    }
?>
</body>
</html>