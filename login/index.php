<?php
include __DIR__ . '/../app.php';

$error = "";

if (filter_input(INPUT_SERVER, "REQUEST_METHOD") == "POST") {

    $myusername = filter_input(INPUT_POST, "username");
    $mypassword = sha1(filter_input(INPUT_POST, "password") ?? '');

    $stmt = $pdo->prepare('SELECT id FROM staff WHERE username = :username AND password = :password');
    $stmt->execute([
        ':username' => $myusername,
        ':password' => $mypassword,
    ]);
    $row = $stmt->fetch();

    if ($row) {
        session_regenerate_id(true);
        $_SESSION['login_user'] = $myusername;
        header("Location: ../admin");
        exit;
    } else {
        $error = "Your Login Name or Password is invalid";
    }
}
?>

<html>
    <head>
        <title>Login Page</title>
        <style> 
            body {
                background-image: url('.jpg');
                background-repeat: no-repeat;
                background-attachment: fixed;
                background-position: center;
                background-size:cover;
            }

            div.middle-div {
                position:fixed;
                top:40%;
                left:40%;
                width : 20%;
            }
        </style>
    </head>

    <body>
        <div class='middle-div' >
            <div style = "width:350px; border: solid 1px #333333; " align = "left">
                <div style = "background-color:#333333; color:#FFFFFF; padding:3px;"><b>Login</b></div>

                <div style = "margin:30px">

                    <form action = "" method = "POST">
                        <table>
                            <tr>
                                <td align="right">Username:</td>
                                <td align="left"><input type="text" name="username" /></td>
                            </tr>
                            <tr>
                                <td align="right">Password:</td>
                                <td align="left"><input type="password" name="password" /></td>
                            </tr>
                            <tr>
                                <td align="right"></td>
                                <td align="left"><input type="submit"  value = " Log in " /></td>
                            </tr>
                        </table>
                    </form>
		<div style="font-size:11px; color:#cc0000; margin-top:10px"><?= htmlspecialchars($error) ?></div>
                </div>
            </div>
        </div>
    </body>
</html> 