<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Luyện tập trắc nghiệm</title>
    <style>
        :root { --muted: #64748b; --navy: #1e3a8a; }
        body { font-family: Arial, sans-serif; background: #f1f5f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card.auth-box { background: #fff; padding: 28px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); width: 100%; max-width: 380px; }
        .seg { display: flex; background: #e2e8f0; border-radius: 8px; padding: 4px; margin-bottom: 20px; }
        .seg button { flex: 1; border: none; background: transparent; padding: 8px; border-radius: 6px; cursor: pointer; font-weight: bold; color: #475569; }
        .seg button.active { background: #fff; color: #0f172a; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .field { margin-bottom: 14px; }
        .field label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 6px; color: #334155; }
        .field input { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        .btn-full { width: 100%; padding: 11px; background: var(--navy); color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; margin-top: 6px; }
        .btn-full:hover { opacity: 0.9; }
    </style>
</head>
<body>

    <div id="view-auth"></div>

    <script>
        class AuthForm {
            constructor(app) {
                this.app = app;
                this.mode = "login";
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
                    <h2 style="text-align:center;margin:0 0 6px;">${reg ? "Tạo tài khoản" : "Chào mừng trở lại"}</h2>
                    <p style="text-align:center;margin:0 0 20px;color:var(--muted);font-size:13.5px;">Luyện tập trắc nghiệm theo chủ đề</p>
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
                  
                    if (this.app) {
                        this.app.setUser(name || user);
                        this.app.go("topics");
                    } else {
                        alert((reg ? "Đăng ký" : "Đăng nhập") + " thành công với tài khoản: " + (name || user));
                    }
                };
            }
        }

        const authForm = new AuthForm();
        authForm.render();
    </script>

</body>
</html>
