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
        <p style="text-align:center;margin:0 0 20px;color:var(--muted);font-size:13.5px;">Luyện tập trắc nghiệm theo chủ đề.</p>
        <form id="authForm">
          ${reg ? `<div class="field"><label>Họ và tên</label><input id="aName" placeholder="Nguyễn Thị Như Quỳnh" required /></div>` : ""}
          <div class="field"><label>Email / Tên đăng nhập</label><input id="aUser" placeholder="sinhvien@hnmu.edu.vn" required /></div>
          <div class="field"><label>Mật khẩu</label><input type="password" id="aPass" placeholder="••••••••" required /></div>
          <button type="submit" class="btn btn-navy btn-full">${reg ? "Đăng ký →" : "Đăng nhập →"}</button>
        </form>
      </div>`;

    this.el.querySelector("#tabLogin").onclick = () => { this.mode = "login"; this.render(); };
    this.el.querySelector("#tabRegister").onclick = () => { this.mode = "register"; this.render(); };
    this.el.querySelector("#authForm").onsubmit = (e) => {
      e.preventDefault();
      const name = this.el.querySelector("#aName")?.value.trim();
      const user = this.el.querySelector("#aUser").value.trim();
      this.app.setUser(name || user);
      this.app.go("topics");
    };
  }
}