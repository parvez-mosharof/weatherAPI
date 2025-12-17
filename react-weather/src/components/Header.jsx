import { useEffect, useState } from "react";

function Header() {
  const [user, setUser] = useState(null);

  // Check login state
  useEffect(() => {
    fetch("http://127.0.0.1:8000/api/user", {
      credentials: "include",
    })
      .then((res) => (res.ok ? res.json() : null))
      .then((data) => setUser(data))
      .catch(() => setUser(null));
  }, []);

  return (
    <header
      style={{
        backgroundColor: "#1f2937",
        padding: "12px 24px",
        display: "flex",
        justifyContent: "space-between",
        alignItems: "center",
      }}
    >
      {/* Logo */}
      <h1
        style={{
          color: "#10b981",
          fontSize: "24px",
          fontWeight: "700",
          margin: 0,
        }}
      >
        SEEEarth
      </h1>

      {/* Auth Section */}
      <div style={{ display: "flex", gap: "16px", alignItems: "center" }}>
        {user ? (
          <>
            <span style={{ color: "#fff" }}>
              {user.name}
            </span>

            {/* Profile (Laravel Blade) */}
            <a
              href="/dashboard"
              style={{ color: "#fff", textDecoration: "none" }}
            >
              Profile
            </a>

            {/* REAL Laravel Logout */}
            <form method="POST" action="/logout">
              <input
                type="hidden"
                name="_token"
                value={document
                  .querySelector('meta[name="csrf-token"]')
                  ?.getAttribute("content")}
              />
              <button
                type="submit"
                style={{
                  backgroundColor: "#ef4444",
                  color: "#fff",
                  border: "none",
                  padding: "6px 12px",
                  borderRadius: "4px",
                  cursor: "pointer",
                }}
              >
                Logout
              </button>
            </form>
          </>
        ) : (
          <>
            <a
              href="/login"
              style={{ color: "#fff", textDecoration: "none" }}
            >
              Login
            </a>
            <a
              href="/register"
              style={{ color: "#fff", textDecoration: "none" }}
            >
              Register
            </a>
          </>
        )}
      </div>
    </header>
  );
}

export default Header;
