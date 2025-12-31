<?php
session_start();

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Mailer.php';

use Core\Mailer;   // ⭐ DÒNG QUAN TRỌNG

header('Content-Type: application/json; charset=utf-8');


$pdo = Database::getInstance();
$action = $_GET[ 'action' ] ?? '';
$data = json_decode( file_get_contents( 'php://input' ), true );

function res( $data, $code = 200 ) {
    http_response_code( $code );
    echo json_encode( $data );
    exit;
}

function requireLogin() {
    if ( !isset( $_SESSION[ 'user' ] ) || !is_array( $_SESSION[ 'user' ] ) ) {
        res( [ 'msg' => 'Unauthorized' ], 401 );
    }
}

switch ( $action ) {

    case 'register':
    if (
        empty( $data[ 'email' ] ) ||
        empty( $data[ 'username' ] ) ||
        empty( $data[ 'password' ] ) ||
        empty( $data[ 'confirm' ] ) ||
        empty( $data[ 'age' ] )
    ) {
        res( [ 'msg' => 'Thiếu dữ liệu' ], 400 );
    }

    if ( $data[ 'password' ] !== $data[ 'confirm' ] ) {
        res( [ 'msg' => 'Mật khẩu không khớp' ], 400 );
    }

    $stmt = $pdo->prepare( 'SELECT id FROM users WHERE email=?' );
    $stmt->execute( [ $data[ 'email' ] ] );
    if ( $stmt->fetch() ) {
        res( [ 'msg' => 'Email đã tồn tại' ], 400 );
    }

    $otp = rand( 100000, 999999 );

    $pdo->prepare( "
  INSERT INTO users (email, username, password, age, otp_code, otp_expires)
  VALUES (?, ?, ?, ?, ?, DATE_ADD(NOW(), INTERVAL 5 MINUTE))
" )->execute( [
        $data[ 'email' ],
        $data[ 'username' ],
        password_hash( $data[ 'password' ], PASSWORD_BCRYPT ),
        ( int )$data[ 'age' ],
        $otp
    ] );

    if ( !Mailer::sendOtp( $data[ 'email' ], $otp ) ) {
        res( [ 'msg' => 'Không gửi được email OTP' ], 500 );
    }

    res( [ 'msg' => 'OTP_SENT' ] );

    break;

    case 'verify-otp':
    $stmt = $pdo->prepare( "
        SELECT id FROM users
        WHERE email=? AND otp_code=? AND otp_expires > NOW()
    " );
    $stmt->execute( [ $data[ 'email' ], $data[ 'otp' ] ] );

    if ( !$stmt->fetch() ) {
        res( [ 'msg' => 'OTP không hợp lệ' ], 400 );
    }

    $pdo->prepare( "
        UPDATE users SET otp_code=NULL, otp_expires=NULL
        WHERE email=?
    " )->execute( [ $data[ 'email' ] ] );

    res( [ 'msg' => 'REGISTER_SUCCESS' ] );
    break;

    case 'login':
    $stmt = $pdo->prepare( 'SELECT * FROM users WHERE email=?' );
    $stmt->execute( [ $data[ 'email' ] ] );
    $user = $stmt->fetch( PDO::FETCH_ASSOC );

    if ( !$user || !password_verify( $data[ 'password' ], $user[ 'password' ] ) ) {
        res( [ 'msg' => 'Sai thông tin' ], 401 );
    }

    $_SESSION[ 'user' ] = [
        'id' => $user[ 'id' ],
        'email' => $user[ 'email' ],
        'username' => $user[ 'username' ]
    ];

    res( [ 'msg' => 'OK' ] );
    break;

    case 'logout':
    session_destroy();
    res( [ 'msg' => 'LOGGED_OUT' ] );
    break;

    case 'forgot':
    $stmt = $pdo->prepare( 'SELECT id FROM users WHERE email=?' );
    $stmt->execute( [ $data[ 'email' ] ] );
    if ( !$stmt->fetch() ) {
        res( [ 'msg' => 'Email không tồn tại' ], 400 );
    }

    $otp = rand( 100000, 999999 );

    $pdo->prepare( "
  UPDATE users
  SET otp_code=?, otp_expires=DATE_ADD(NOW(), INTERVAL 5 MINUTE)
  WHERE email=?
" )->execute( [ $otp, $data[ 'email' ] ] );

    if ( !Mailer::sendOtp( $data[ 'email' ], $otp ) ) {
        res( [ 'msg'=>'Không gửi được OTP' ], 500 );
    }

    res( [ 'msg'=>'OTP_SENT' ] );

    break;

    case 'reset':
    if ( $data[ 'new' ] !== $data[ 'confirm' ] ) {
        res( [ 'msg' => 'Mật khẩu không khớp' ], 400 );
    }

    $stmt = $pdo->prepare( "
        SELECT id FROM users
        WHERE email=? AND otp_code=? AND otp_expires > NOW()
    " );
    $stmt->execute( [ $data[ 'email' ], $data[ 'otp' ] ] );

    if ( !$stmt->fetch() ) {
        res( [ 'msg' => 'OTP sai hoặc hết hạn' ], 400 );
    }

    $pdo->prepare( "
        UPDATE users
        SET password=?, otp_code=NULL, otp_expires=NULL
        WHERE email=?
    " )->execute( [
        password_hash( $data[ 'new' ], PASSWORD_BCRYPT ),
        $data[ 'email' ]
    ] );

    res( [ 'msg' => 'RESET_SUCCESS' ] );
    break;

    case 'change-password':
    requireLogin();

    $stmt = $pdo->prepare( 'SELECT password FROM users WHERE id=?' );
    $stmt->execute( [ $_SESSION[ 'user' ][ 'id' ] ] );
    $user = $stmt->fetch( PDO::FETCH_ASSOC );

    if ( !password_verify( $data[ 'old' ], $user[ 'password' ] ) ) {
        res( [ 'msg' => 'Sai mật khẩu cũ' ], 400 );
    }

    $pdo->prepare( "
        UPDATE users SET password=?
        WHERE id=?
    " )->execute( [
        password_hash( $data[ 'new' ], PASSWORD_BCRYPT ),
        $_SESSION[ 'user' ][ 'id' ]
    ] );

    res( [ 'msg' => 'CHANGE_PASSWORD_SUCCESS' ] );
    break;

    case 'orders':
    requireLogin();

    $stmt = $pdo->prepare( "
        SELECT id, total, created_at
        FROM transactions
        WHERE user_id=?
        ORDER BY created_at DESC
    " );
    $stmt->execute( [ $_SESSION[ 'user' ][ 'id' ] ] );

    res( $stmt->fetchAll( PDO::FETCH_ASSOC ) );
    break;

    default:
    res( [ 'msg' => 'Action not found' ], 404 );
}
