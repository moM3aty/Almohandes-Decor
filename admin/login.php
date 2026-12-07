<?php
// admin/login.php
require_once __DIR__ . '/../config.php';

if (is_admin_logged_in()) {
    header('Location: index.php');
    exit;
}

// معالجة طلب تسجيل الدخول عبر AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');

    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf($token)) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'انتهت صلاحية الجلسة، يرجى تحديث الصفحة والمحاولة مجدداً.']);
        exit;
    }

    // حماية ضد محاولات التخمين (Brute-Force Protection)
    $_SESSION['login_attempts'] = $_SESSION['login_attempts'] ?? 0;
    $_SESSION['lockout_until']  = $_SESSION['lockout_until'] ?? 0;

    if (time() < $_SESSION['lockout_until']) {
        $remaining = $_SESSION['lockout_until'] - time();
        http_response_code(429);
        echo json_encode([
            'status'  => 'error',
            'message' => "تم إيقاف المحاولات مؤقتاً للحماية. يرجى الانتظار {$remaining} ثانية."
        ]);
        exit;
    }

    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        http_response_code(422);
        echo json_encode(['status' => 'error', 'message' => 'يرجى إدخال اسم المستخدم وكلمة المرور.']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT id, username, full_name, password_hash FROM admins WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id']       = (int)$admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_name']     = $admin['full_name'];
        $_SESSION['login_attempts'] = 0;
        $_SESSION['lockout_until']  = 0;

        $upd = $pdo->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?");
        $upd->execute([$admin['id']]);

        echo json_encode([
            'status'   => 'success',
            'message'  => 'مرحباً بك يا ' . $admin['full_name'],
            'redirect' => 'index.php'
        ]);
        exit;
    }

    $_SESSION['login_attempts']++;
    if ($_SESSION['login_attempts'] >= 5) {
        $_SESSION['lockout_until']  = time() + 120;
        $_SESSION['login_attempts'] = 0;
    }

    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'بيانات الدخول غير صحيحة، تأكد من اسم المستخدم وكلمة المرور.']);
    exit;
}

$settings = get_all_settings($pdo);
$brandName = s($settings, 'nav_brand', 'المهندس للأثاث والديكور');
$loggedOut = isset($_GET['logged_out']);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول | لوحة تحكم <?= e($brandName) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --gold: #d4a85f;
            --gold-light: #f5d99e;
            --gold-dark: #9e7332;
            --bg: #0a0807;
            --card: rgba(24, 20, 16, 0.78);
            --txt: #f5efe6;
            --muted: #a69b8d;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Cairo', sans-serif;
            background: var(--bg);
            color: var(--txt);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.35;
            pointer-events: none;
            animation: floatOrb 14s ease-in-out infinite;
        }
        .orb-1 {
            width: 450px; height: 450px;
            background: radial-gradient(circle, #d4a85f, #7a4b19);
            top: -120px; right: -100px;
        }
        .orb-2 {
            width: 380px; height: 380px;
            background: radial-gradient(circle, #8a5620, #38200a);
            bottom: -100px; left: -80px;
            animation-delay: -7s;
        }
        .grid-bg {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(212, 168, 95, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(212, 168, 95, 0.04) 1px, transparent 1px);
            background-size: 42px 42px;
            mask-image: radial-gradient(circle at center, black 40%, transparent 90%);
            -webkit-mask-image: radial-gradient(circle at center, black 40%, transparent 90%);
            pointer-events: none;
        }
        @keyframes floatOrb {
            50% { transform: translate(35px, -40px) scale(1.12); }
        }
        .login-wrap {
            position: relative;
            z-index: 5;
            width: 100%;
            max-width: 450px;
            animation: cardAppear 0.8s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        @keyframes cardAppear {
            from { opacity: 0; transform: translateY(35px) scale(0.96); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .login-card {
            background: var(--card);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            border: 1px solid rgba(212, 168, 95, 0.24);
            border-radius: 28px;
            padding: 44px 36px 36px;
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.65), inset 0 1px 0 rgba(255, 255, 255, 0.08);
            position: relative;
            overflow: hidden;
        }
        .login-card::before {
            content: "";
            position: absolute;
            top: 0; right: 15%; left: 15%;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
        }
        .brand-emblem {
            width: 74px; height: 74px;
            margin: 0 auto 18px;
            border-radius: 22px;
            background: linear-gradient(135deg, rgba(212, 168, 95, 0.2), rgba(212, 168, 95, 0.04));
            border: 1px solid rgba(212, 168, 95, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--gold);
            box-shadow: 0 12px 30px rgba(212, 168, 95, 0.18);
            animation: pulseGlow 3s infinite;
        }
        @keyframes pulseGlow {
            50% { box-shadow: 0 12px 40px rgba(212, 168, 95, 0.36); transform: translateY(-2px); }
        }
        .login-head {
            text-align: center;
            margin-bottom: 32px;
        }
        .login-head h1 {
            font-size: 1.55rem;
            font-weight: 900;
            background: linear-gradient(90deg, var(--gold), var(--gold-light), var(--gold));
            background-size: 200%;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 6px;
        }
        .login-head p {
            color: var(--muted);
            font-size: 0.92rem;
        }
        .field {
            margin-bottom: 20px;
        }
        .field label {
            display: block;
            font-size: 0.88rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: #e3d7c6;
        }
        .input-box {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-box i.prefix {
            position: absolute;
            right: 16px;
            color: var(--gold);
            font-size: 1rem;
            pointer-events: none;
            transition: 0.3s;
        }
        .input-box input {
            width: 100%;
            background: rgba(12, 10, 8, 0.75);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            padding: 14px 46px 14px 44px;
            color: var(--txt);
            font-family: inherit;
            font-size: 0.98rem;
            outline: none;
            transition: 0.3s;
        }
        .input-box input:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 4px rgba(212, 168, 95, 0.14);
            background: rgba(16, 13, 10, 0.95);
        }
        .toggle-pass {
            position: absolute;
            left: 14px;
            background: none;
            border: none;
            color: var(--muted);
            cursor: pointer;
            font-size: 1rem;
            padding: 4px;
            transition: 0.25s;
        }
        .toggle-pass:hover { color: var(--gold); }
        .btn-login {
            width: 100%;
            margin-top: 8px;
            padding: 15px;
            border: none;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--gold), #b9873c);
            color: #0e0c0a;
            font-family: inherit;
            font-size: 1.05rem;
            font-weight: 900;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: 0.35s;
            box-shadow: 0 12px 28px rgba(212, 168, 95, 0.28);
        }
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 36px rgba(212, 168, 95, 0.42);
            filter: brightness(1.06);
        }
        .btn-login:disabled {
            opacity: 0.65;
            cursor: not-allowed;
            transform: none;
        }
        .back-site {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 24px;
            color: var(--muted);
            text-decoration: none;
            font-size: 0.9rem;
            transition: 0.3s;
        }
        .back-site:hover { color: var(--gold); }
        .swal2-popup {
            font-family: 'Cairo', sans-serif !important;
            background: #17130f !important;
            color: #f3ece1 !important;
            border: 1px solid rgba(212, 168, 95, 0.35) !important;
            border-radius: 22px !important;
        }
    </style>
</head>
<body>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="grid-bg"></div>

    <div class="login-wrap">
        <div class="login-card">
            <div class="brand-emblem">
                <i class="fa-solid fa-crown"></i>
            </div>
            <div class="login-head">
                <h1><?= e($brandName) ?></h1>
                <p>بوابة الإدارة والتحكم الكامل بالموقع</p>
            </div>

            <form id="loginForm" autocomplete="on">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                <div class="field">
                    <label for="username">اسم المستخدم</label>
                    <div class="input-box">
                        <i class="fa-solid fa-user-shield prefix"></i>
                        <input type="text" id="username" name="username" placeholder="أدخل اسم المستخدم" required autofocus>
                    </div>
                </div>

                <div class="field">
                    <label for="password">كلمة المرور</label>
                    <div class="input-box">
                        <i class="fa-solid fa-lock prefix"></i>
                        <input type="password" id="password" name="password" placeholder="••••••••" required>
                        <button type="button" class="toggle-pass" id="togglePass" aria-label="إظهار كلمة المرور">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login" id="submitBtn">
                    <span>تسجيل الدخول للوحة</span>
                    <i class="fa-solid fa-arrow-left"></i>
                </button>
            </form>

            <a href="../index.php" class="back-site">
                <i class="fa-solid fa-globe"></i>
                <span>العودة إلى الصفحة الرئيسية للموقع</span>
            </a>
        </div>
    </div>

    <script>
        const togglePass = document.getElementById('togglePass');
        const passInput  = document.getElementById('password');
        togglePass.addEventListener('click', () => {
            const isPass = passInput.type === 'password';
            passInput.type = isPass ? 'text' : 'password';
            togglePass.innerHTML = isPass
                ? '<i class="fa-regular fa-eye-slash"></i>'
                : '<i class="fa-regular fa-eye"></i>';
        });

        <?php if ($loggedOut): ?>
        Swal.fire({
            toast: true,
            position: 'top-start',
            icon: 'success',
            title: 'تم تسجيل الخروج بأمان',
            showConfirmButton: false,
            timer: 2800,
            timerProgressBar: true
        });
        <?php endif; ?>

        const loginForm = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');

        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const originalHTML = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i><span>جاري التحقق...</span>';

            try {
                const fd = new FormData(loginForm);
                const res = await fetch('login.php', { method: 'POST', body: fd });
                const data = await res.json();

                if (data.status === 'success') {
                    await Swal.fire({
                        icon: 'success',
                        title: 'تم الدخول بنجاح!',
                        text: data.message,
                        timer: 1300,
                        showConfirmButton: false,
                        timerProgressBar: true
                    });
                    window.location.href = data.redirect || 'index.php';
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'تعذر تسجيل الدخول',
                        text: data.message || 'تأكد من البيانات المدخلة',
                        confirmButtonText: 'حسناً',
                        confirmButtonColor: '#d4a85f'
                    });
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalHTML;
                }
            } catch (err) {
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ في الاتصال',
                    text: 'تعذر الاتصال بالخادم، حاول مرة أخرى.',
                    confirmButtonText: 'إغلاق',
                    confirmButtonColor: '#d4a85f'
                });
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalHTML;
            }
        });
    </script>
</body>
</html>