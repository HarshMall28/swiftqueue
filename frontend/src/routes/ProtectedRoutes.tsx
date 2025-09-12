import { useEffect, useState } from "react";
import type { ReactNode } from "react";
import { Navigate } from "react-router-dom";
import axios from "axios";

interface ProtectedRouteProps {
  children: ReactNode;
}

export default function ProtectedRoute({
  children,
}: ProtectedRouteProps) {
  const [auth, setAuth] = useState<boolean | null>(null);

  useEffect(() => {
    axios
      .get("http://localhost:8000/check", { withCredentials: true })
      .then(() => setAuth(true))
      .catch(() => setAuth(false));
  }, []);

  if (auth === null) {
    return <p>Loading...</p>;
  }

  if (!auth) {
    return <Navigate to="/" replace />;
  }

  return children;
}
