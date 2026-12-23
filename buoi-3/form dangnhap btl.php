<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quizz Trắc Nghiệm Theo Chủ Đề</title>
    <style>
        :root {
            --navy: #0f172a;
            --navy-light: #1e293b;
            --muted: #64748b;
            --border: #e2e8f0;
            --bg: #f4f6f9;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Arial, sans-serif; }
        body { background-color: var(--bg); color: #0f172a; min-height: 100vh; display: flex; flex-direction: column; }

        /* Thanh Navbar trên cùng */
        .navbar {
            background-color: var(--navy);
            color: #fff;
            height: 56px;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 0.3px;
        }
        .brand-logo {
            background: #fff;
            color: var(--navy);
            width: 24px;
            height: 24px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 14px;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .nav-links a {
            color: #cbd5e1;
            text-decoration: none;
            font-size: 13px;
            padding: 6px 14px;
            border-radius: 6px;
            font-weight: 500;
            transition: 0.2s;
        }
        .nav-links a:hover { color: #fff; background: rgba(255,255,255,0.08); }
        .nav-links a.active {
            background: #fff;
            color: var(--navy);
            font-weight: 600;
        }
        .nav-user {
            background: var(--navy-light);
            border: 1px solid #334155;
            color: #e2e8f0;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12.5px;
        }

        /* Vùng nội dung chính */
        .main-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding-top: 48px;
            padding-bottom: 40px;
        }

        /* Card Form */
        .card.auth-box {
            background: #fff;
            width: 100%;
            max-width: 420px;
            padding: 28px 32px 32px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid #eef2f6;
        }

        /* Tab Đăng nhập / Đăng ký gạch chân */
        .seg {
            display: flex;
            border-bottom: 1px solid var(--border);
            margin-bottom: 24px;
        }
        .seg button {
            flex: 1;
            background: none;
            border: none;
            border-bottom: 2px solid transparent;
            padding: 10px 0;
            font-size: 14px;
            font-weight: 600;
            color: var(--muted);
            cursor: pointer;
            margin-bottom: -1px;
            transition: 0.2s;
        }
        .seg button.active {
            color: var(--navy);
            border-bottom-color: var(--navy);
        }

        /* Tiêu đề & Input */
        .auth-title { text-align: center; font-size: 22px; font-weight: 700; margin-bottom: 6px; color: #0f172a; }
        .auth-sub { text-align: center; color: var(--muted); font-size: 13.5px; margin-bottom: 22px; }
        .field { margin-bottom: 16px; }
        .field label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #1e293b; }
        .field input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }
        .field input:focus { border-color: var(--navy); }
        .field input::placeholder { color: #94a3b8; }

        /* Nút Submit */
        .btn-navy {
            width: 100%;
            padding: 12px;
            background: var(--navy);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 6px;
            transition: background 0.2s;
        }
        .btn-navy:hover { background: #1e293b; }
    </style>
</head>
<body>

    <!-- Thanh điều hướng phía trên -->
    <header class="navbar">
        <div class="nav-brand">
            <span class="brand-logo">Q</span>
            <span>QUIZZ TRẮC NGHIỆM THEO CHỦ ĐỀ</span>
        </div>
        <nav class="nav-links">
            <a href="#" class="active">Đăng nhập</a>
            <a href="#">Chọn chủ đề</a>
            <a href="#">Làm bài</a>
            <a href="#">Kết quả</a>
            <a href="#">Quản lý CRUD</a>
        </nav>
        <div class="nav-user" id="userBadge">Xin chào, quynh@hnmu.edu.vn</div>
    </header>

    <!-- Vùng hiển thị Form -->
    <main class="main-container">
        <div id="view-auth" style="width: 100%; display: flex; justify-content: center;"></div>
    </main>

    <script>
        class AuthForm {
            constructor(app) {
                this.app = app;
                this.mode = "register"; // Mặc định mở tab Đăng ký giống ảnh, đổi thành "login" nếu muốn mở Đăng nhập trước
                this.el = document.getElementById("view-auth");
            }

            render() {
                if (!this.el) return;
                const reg = this.mode === "register";
                this.el.innerHTML = `
                <div class="card auth-box">
                    <div class="seg">
                        <button type="button" class="${!reg ? "active" : ""}" id="tabLogin">Đăng nhập</button>
                        <button type="button" class="${reg ? "active" : ""}" id="tabRegister">Đăng ký</button>
                    </div>
                    <h2 class="auth-title">${reg ? "Tạo tài khoản" : "Chào mừng trở lại"}</h2>
                    <p class="auth-sub">Luyện tập trắc nghiệm theo chủ đề.</p>
                    <form id="authForm">
                        ${reg ? `<div class="field"><label>Họ và tên</label><input id="aName" placeholder="Nguyễn Thị Như Quỳnh" required></div>` : ""}
                        <div class="field"><label>Email / Tên đăng nhập</label><input id="aUser" placeholder="sinhvien@hnmu.edu.vn" required></div>
                        <div class="field"><label>Mật khẩu</label><input type="password" id="aPass" placeholder="••••••••" required></div>
                        <button type="submit" class="btn btn-navy btn-full">${reg ? "Đăng ký →" : "Đăng nhập →"}</button>
                    </form>
                </div>`;

                this.el.querySelector("#tabLogin").onclick = () => { this.mode = "login"; this.render(); };
                this.el.querySelector("#tabRegister").onclick = () => { this.mode = "register"; this.render(); };
                this.el.querySelector("#authForm").onsubmit = (e) => {
                    e.preventDefault();
                    const name = this.el.querySelector("#aName")?.value.trim();
                    const user = this.el.querySelector("#aUser").value.trim();
                    
                    // Cập nhật tên hiển thị góc phải trên thanh navbar
                    document.getElementById("userBadge").textContent = "Xin chào, " + user;

                    if (this.app) {
                        this.app.setUser(name || user);
                        this.app.go("topics");
                    } else {
                        alert((reg ? "Đăng ký" : "Đăng nhập") + " thành công: " + (name || user));
                    }
                };
            }
        }

        const authForm = new AuthForm();
        authForm.render();
    </script>

</body>
</html>
