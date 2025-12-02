<?php
include_once('config.php');
$requestMethod = $_SERVER["REQUEST_METHOD"];
//อ่านข้อมูลที่ส่งมาแล้วเก็บไว้ที่ตัวแปร data
$data = file_get_contents("php://input");
//แปลงข้อมูลที่อ่านได้ เป็น array แล้วเก็บไว้ที่ตัวแปร result
$Post = json_decode($data, true);

if ($requestMethod == "GET") {
}

function generateToken($username)
{
    $date = date("YmdHis");
    $raw = $username . "|Fac4" . $date . "|" . bin2hex(random_bytes(5));
    return hash('sha256', $raw); // ใช้ SHA-256
}
function requireTokenAndParams($conn, array $requiredParams, $Post)
{
    $token = getBearerToken();
    $userInfo = getUserByToken($conn, $token);
    if (empty($userInfo)) {
        http_response_code(401);
        echo json_encode(['message' => 'Unauthorized']);
        exit;
    }
    foreach ($requiredParams as $param) {
        if (empty($Post[$param])) {
            http_response_code(400);
            echo json_encode(['message' => "Missing parameter: {$param}"]);
            exit;
        }
    }

    // คืนค่า token, user info และค่าพารามิเตอร์ที่ตรวจแล้ว
    $values = [];
    foreach ($requiredParams as $param) {
        $values[$param] = $Post[$param];
    }

    return [$userInfo, $values];
}
function getUserByToken($conn, $token)
{
    $data = [];
    try {
        $sql = "SELECT [user_ID]
            ,[name_user]
            ,[user_type]
        FROM [User_Management].[dbo].[user_shopfloor] 
        where token = ?";
        $params = array($token);
        $options = array("Scrollable" => SQLSRV_CURSOR_KEYSET);
        $result = sqlsrv_query($conn, $sql, $params, $options);
        if ($result === false) {
            throw new Exception(print_r(sqlsrv_errors(), true));
        }
        $answer = sqlsrv_num_rows($result);
        if ($answer > 0) {
            while ($show = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
                $data[] = $show;
            }
        }
        return $data;
    } catch (Exception $e) {
        http_response_code(500); // Internal Server Error
        echo json_encode([
            "status" => "error",
            "message" => $e->getMessage()
        ]);
        die();
    }
}
function updateUserToken($username, $token)
{
    global $connUsermanagement;

    $maxRetries = 3;
    $attempt = 0;
    $success = false;

    while ($attempt < $maxRetries && !$success) {
        $attempt++;

        $sql = "UPDATE [user_shopfloor] SET token = ? WHERE user_ID = ?";
        $stmt = @sqlsrv_query($connUsermanagement, $sql, array($token, $username));

        if ($stmt === false) {
            // ตรวจสอบถ้าเกิด timeout หรือ error เฉพาะ
            $errors = sqlsrv_errors();
            if ($errors) {
                foreach ($errors as $error) {
                    // ถ้าข้อความ error เกี่ยวกับ timeout
                    if (strpos(strtolower($error['message']), 'timeout') !== false) {
                        // รอ 0.5 วินาทีก่อน retry
                        usleep(500000);
                        continue;
                    }
                }
            }

            // ถ้า error ไม่เกี่ยวกับ timeout ให้ออกทันที
            break;
        } else {
            $success = true;
        }
    }

    if (!$success) {
        // บันทึก log หรือจัดการกรณีล้มเหลวได้ที่นี่
        // กำหนดชื่อไฟล์ log
        $logFile = 'Error_log.txt';

        // ข้อความที่จะบันทึก พร้อมเวลาปัจจุบัน
        $timestamp = date("Y-m-d H:i:s");
        $logMessage = "[{$timestamp}] Update token failed for user: $username after $attempt attempts.\n";

        // บันทึกลงไฟล์ (ถ้ามีไฟล์อยู่แล้วจะต่อข้อความใหม่)
        file_put_contents($logFile, $logMessage, FILE_APPEND);
    }
}
function findUser($username, $password)
{
    global $connUsermanagement;
    $data = [];

    $sql = "SELECT TOP (1) [EmployeeCode] AS [user_ID]
            ,[LocalName] AS [name_user]
            ,[user_type]
            FROM [dbo].[UserLogin]
            WHERE CONVERT(VARCHAR, DECRYPTBYPASSPHRASE('KEY', [user_passowrd])) = ?
            AND EmployeeCode = ?";
    $result = sqlsrv_query($connUsermanagement, $sql, array($password, $username), array("Scrollable" => SQLSRV_CURSOR_KEYSET));

    if ($result && sqlsrv_num_rows($result)) {
        while ($show = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
            array_push($data, $show);
        }
    }

    return $data;
}
if ($requestMethod == "POST") {

    switch ($Post["function"]) {
        case 'login':
            # code...
            if (empty($Post['username']) || empty($Post['password'])) {
                http_response_code(400);
                echo json_encode(['message' => 'ข้อมูลผิดพลาด']);
                return;
            }

            $username = $Post['username'];
            $password = $Post['password'];
            $user = findUser($username, $password);

            if ($user) {
                // generate token
                $token = generateToken($username);

                // update token in database
                updateUserToken($username, $token);

                // append token to user response
                $user[0]['token'] = $token;

                http_response_code(200);
                echo json_encode($user[0]);
                return;
            }

            http_response_code(400);
            echo json_encode(['message' => 'Login fail']);
            return;
        case 'getatcnum':
            $token = getBearerToken();
            $userInfo = getUserByToken($connUsermanagement, $token);
            if (empty($Post['atcNum'])) {
                http_response_code(400);
                echo json_encode(['message' => 'Data failed']);
                return;
            }
            // Get all lot
            http_response_code(200);
            echo json_encode($process);
            return;
        case "sampleTest":
            [$userInfo, $params] = requireTokenAndParams($connUsermanagement, ['atcLot', 'batch', 'qty', 'samplenumber', 'qr', 'processorder', 'matcode', 'strtime', 'matdocgr', 'userId'], $Post);
            // ฟังก์ชั่นหลัก
            // Check qrcode if tested return;
            http_response_code(200);
            echo json_encode(['message' => 'หักเทส Qr-code ' . $Post['qr'] . ' สำเร็จ']);
            return;
        default:
            # code...
            break;
    }
}
if ($requestMethod == "PUT") {
}
