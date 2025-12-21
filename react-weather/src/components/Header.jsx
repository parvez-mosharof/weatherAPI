import { useEffect, useState } from "react";
import { Link } from "react-router-dom";

function Header() {
  const [user, setUser] = useState(null);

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
      <h1 style={{ color: "#10b981", fontSize: "24px", fontWeight: "700" }}>
        SEEEarth
      </h1>

      <div style={{ display: "flex", gap: "16px", alignItems: "center" }}>
        {user ? (
          <>
            <span style={{ color: "#fff" }}>{user.name}</span>

            {/* React SPA pages */}
            <Link to="/dashboard" style={{ color: "#fff" }}>
              Dashboard
            </Link>

            <Link to="/profile" style={{ color: "#fff" }}>
              Profile
            </Link>

            {/* Laravel logout */}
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
            {/* Laravel pages MUST be <a> */}
            <a href="/login" style={{ color: "#fff" }}>
              Login
            </a>
            <a href="/register" style={{ color: "#fff" }}>
              Register
            </a>
          </>
        )}
      </div>
    </header>
  );
}

export default Header;
