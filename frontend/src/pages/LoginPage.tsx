import { useState } from "react";
import { useNavigate } from "react-router-dom";
import Header from "../components/Header";
import Footer from "../components/Footer";
import { loginUser, registerUser } from "../services/authService";

export default function LoginPage() {
  const [mode, setMode] = useState<"login" | "register">("login");
  const [email, setEmail] = useState("");
  const [name, setName] = useState("");
  const [password, setPassword] = useState("");
  const [confirmPassword, setConfirmPassword] = useState("");
  const [error, setError] = useState("");
  const [loading, setLoading] = useState(false);
  const navigate = useNavigate();

  const validateEmail = (val: string): boolean =>
    /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError("");

    if (!validateEmail(email)) {
      setError("Please enter a valid email address.");
      return;
    }

    if (mode === "register" && password !== confirmPassword) {
      setError("Passwords do not match.");
      return;
    }

    setLoading(true);
    try {
      if (mode === "login") {
        await loginUser(email, password);
        navigate("/courses");
      } else {
        await registerUser(name, email, password);
        // Do not auto-login after registration
        setMode("login");
        setEmail("");
        setPassword("");
        setConfirmPassword("");
        setName("");
        setError("Account created successfully. Please log in.");
      }
    } catch (err: any) {
      setError(
        err?.response?.data?.message || "Something went wrong"
      );
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="min-h-screen flex flex-col bg-[#F6F9FC] text-gray-900 overflow-x-hidden">
      <Header />

      <main className="flex flex-col md:flex-row flex-1 min-h-screen">
        {/* Left hero image */}
        <div
          className="hidden md:flex md:w-1/2 min-h-screen bg-cover bg-center bg-no-repeat"
          style={{ backgroundImage: "url('/hero-image.png')" }}
        />

        {/* Right form panel */}
        <div className="w-full md:w-1/2 flex items-center justify-center px-6 py-12">
          <div className="w-full max-w-md bg-white border border-gray-200 rounded-md shadow-md p-8 min-h-[500px]">
            <div className="mb-6">
              <h2 className="text-2xl font-bold">
                {mode === "login" ? "Welcome Back" : "Register"}
              </h2>
              <p className="text-sm text-gray-600 mt-1">
                {mode === "login"
                  ? "Please login to your admin dashboard"
                  : "Create a new account to access the dashboard"}
              </p>
            </div>

            <form onSubmit={handleSubmit} className="space-y-4">
              {mode === "register" && (
                <div>
                  <label className="block text-sm font-medium text-gray-700">
                    Name
                  </label>
                  <input
                    type="text"
                    value={name}
                    onChange={(e) => setName(e.target.value)}
                    required
                    className="mt-1 w-full border border-gray-300 rounded-md px-3 py-2 text-sm"
                    autoComplete="name"
                  />
                </div>
              )}

              <div>
                <label className="block text-sm font-medium text-gray-700">
                  Email
                </label>
                <input
                  type="email"
                  value={email}
                  onChange={(e) => setEmail(e.target.value)}
                  required
                  className="mt-1 w-full border border-gray-300 rounded-md px-3 py-2 text-sm"
                  autoComplete="email"
                />
              </div>

              <div>
                <label className="block text-sm font-medium text-gray-700">
                  Password
                </label>
                <input
                  type="password"
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  required
                  className="mt-1 w-full border border-gray-300 rounded-md px-3 py-2 text-sm"
                  autoComplete={
                    mode === "login"
                      ? "current-password"
                      : "new-password"
                  }
                />
              </div>

              {mode === "register" && (
                <div>
                  <label className="block text-sm font-medium text-gray-700">
                    Confirm Password
                  </label>
                  <input
                    type="password"
                    value={confirmPassword}
                    onChange={(e) =>
                      setConfirmPassword(e.target.value)
                    }
                    required
                    className="mt-1 w-full border border-gray-300 rounded-md px-3 py-2 text-sm"
                    autoComplete="new-password"
                  />
                </div>
              )}

              {error && (
                <div className="text-sm text-red-600">{error}</div>
              )}

              <div>
                <button
                  type="submit"
                  disabled={loading}
                  className="w-full bg-[#0375D8] text-white px-4 py-2 rounded-md hover:bg-blue-700 transition"
                >
                  {loading
                    ? mode === "login"
                      ? "Logging in..."
                      : "Registering..."
                    : mode === "login"
                    ? "Login"
                    : "Register"}
                </button>
              </div>
            </form>

            <div className="text-sm text-center mt-4 text-gray-600">
              {mode === "login" ? (
                <>
                  Don’t have an account?{" "}
                  <button
                    onClick={() => setMode("register")}
                    className="text-blue-600 underline"
                  >
                    Register
                  </button>
                </>
              ) : (
                <>
                  Already have an account?{" "}
                  <button
                    onClick={() => setMode("login")}
                    className="text-blue-600 underline"
                  >
                    Login
                  </button>
                </>
              )}
            </div>
          </div>
        </div>
      </main>

      <Footer />
    </div>
  );
}
