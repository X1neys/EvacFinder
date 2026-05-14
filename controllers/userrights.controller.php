<?php
class ControllerUserRights {
    static public function ctrUserLogin() {
        if (isset($_POST["loginUser"])) {
            $encryptpass = $_POST["loginPass"];
            $table = 'userrights';
            $item = 'username';
            $value = $_POST["loginUser"];
            $answer = (new ModelUserRights)->mdlGetUserCredentials($table, $item, $value);

            if (!empty($answer) && 
                $answer["username"] == $_POST["loginUser"] && 
                $answer["password"] == $encryptpass) {

                $_SESSION["loggedIn"] = "ok";
                $_SESSION["id"]       = $answer["id"];
                $_SESSION["userid"]   = $answer["userid"];

                echo '<script>
                    window.location = "index.php";
                </script>';

            } else {
                echo '<br><div style="text-align:center;" class="alert alert-danger">
                    Incorrect username or password.
                </div>';
            }
        }
    }

    static public function ctrUserRegister() {
        if (isset($_POST["createAccount"])) {
            $_SESSION["loggedIn"] = "ok";
            $_SESSION["id"] = 1;
            $_SESSION["userid"] = "PUBLIC";
            unset($_SESSION["pending_registration"]);
            echo '<script>
                window.location = "index.php";
            </script>';
            return;
        }

        if (isset($_POST["lguOfficeName"])) {
            // Final LGU registration submission: create account, then log in.
            $pending = $_SESSION["pending_registration"] ?? null;
            $email = $pending["emailAddress"] ?? '';
            $password = $pending["password"] ?? '';
            $confirmPassword = $pending["confirmPassword"] ?? '';

            if (empty($pending) || empty($email) || empty($password) || empty($confirmPassword)) {
                echo '<br><div style="text-align:center;" class="alert alert-danger">
                    Missing registration details. Please start again.
                </div>';
                return;
            }

            if ($password !== $confirmPassword) {
                echo '<br><div style="text-align:center;" class="alert alert-danger">
                    Passwords do not match.
                </div>';
                return;
            }

            $table = 'userrights';
            $item = 'username';
            $value = trim($email);
            $existing = (new ModelUserRights)->mdlGetUserCredentials($table, $item, $value);

            if (!empty($existing)) {
                echo '<br><div style="text-align:center;" class="alert alert-danger">
                    This email is already registered.
                </div>';
                return;
            }

            $userid = strtoupper(substr(uniqid('U'), 0, 5));
            $data = [
                'userid' => $userid,
                'username' => $value,
                'password' => $password,
            ];

            $created = (new ModelUserRights)->mdlRegisterUser($table, $data);

            if ($created) {
                $answer = (new ModelUserRights)->mdlGetUserCredentials($table, $item, $value);
                if (!empty($answer)) {
                    $_SESSION["loggedIn"] = "ok";
                    $_SESSION["id"] = $answer["id"];
                    $_SESSION["userid"] = $answer["userid"];
                    unset($_SESSION["pending_registration"]);
                    echo '<script>
                        window.location = "index.php";
                    </script>';
                    return;
                }
            }

            echo '<br><div style="text-align:center;" class="alert alert-danger">
                Failed to create account. Please try again.
            </div>';
            return;
        }

        if (isset($_POST["emailAddress"]) && isset($_POST["password"])) {
            $email = trim($_POST["emailAddress"]);
            $password = $_POST["password"];
            $confirmPassword = $_POST["confirmPassword"] ?? '';

            if (isset($_GET['route']) && $_GET['route'] === 'register-lgu') {
                // Save first-step registration values and move to LGU details page.
                $_SESSION["pending_registration"] = [
                    'firstName' => trim($_POST["firstName"] ?? ''),
                    'lastName' => trim($_POST["lastName"] ?? ''),
                    'middleInitial' => trim($_POST["middleInitial"] ?? ''),
                    'emailAddress' => $email,
                    'phoneNumber' => trim($_POST["phoneNumber"] ?? ''),
                    'dateOfBirth' => trim($_POST["dateOfBirth"] ?? ''),
                    'region' => trim($_POST["region"] ?? ''),
                    'accountType' => trim($_POST["accountType"] ?? ''),
                    'password' => $password,
                    'confirmPassword' => $confirmPassword,
                ];
                return;
            }

            if (empty($email) || empty($password) || empty($confirmPassword)) {
                echo '<br><div style="text-align:center;" class="alert alert-danger">
                    Please fill out all required fields.
                </div>';
                return;
            }

            if ($password !== $confirmPassword) {
                echo '<br><div style="text-align:center;" class="alert alert-danger">
                    Passwords do not match.
                </div>';
                return;
            }

            $table = 'userrights';
            $item = 'username';
            $value = $email;
            $existing = (new ModelUserRights)->mdlGetUserCredentials($table, $item, $value);

            if (!empty($existing)) {
                echo '<br><div style="text-align:center;" class="alert alert-danger">
                    This email is already registered.
                </div>';
                return;
            }

            $userid = strtoupper(substr(uniqid('U'), 0, 5));
            $data = [
                'userid' => $userid,
                'username' => $email,
                'password' => $password,
            ];

            $created = (new ModelUserRights)->mdlRegisterUser($table, $data);

            if ($created) {
                $answer = (new ModelUserRights)->mdlGetUserCredentials($table, $item, $value);
                if (!empty($answer)) {
                    $_SESSION["loggedIn"] = "ok";
                    $_SESSION["id"] = $answer["id"];
                    $_SESSION["userid"] = $answer["userid"];
                    echo '<script>
                        window.location = "index.php";
                    </script>';
                    return;
                }
            }

            echo '<br><div style="text-align:center;" class="alert alert-danger">
                Failed to create account. Please try again.
            </div>';
        }
    }
}
