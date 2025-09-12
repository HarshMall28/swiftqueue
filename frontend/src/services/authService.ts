import axios from "axios";

const BASE_URL = "http://localhost:8000"; // backend entry point (index.php)

export const loginUser = async (email: string, password: string) => {
  const res = await axios.post(
    `${BASE_URL}/login`,
    { email, password },
    { withCredentials: true }
  );
  return res.data;
};

export const registerUser = async (
  name: string,
  email: string,
  password: string
) => {
  const res = await axios.post(
    `${BASE_URL}/register`,
    { name, email, password },
    { withCredentials: true }
  );
  return res.data;
};

export const logoutUser = async () => {
  const res = await axios.post(
    `${BASE_URL}/logout`,
    {},
    { withCredentials: true }
  );
  return res.data;
};

export const checkAuth = async () => {
  const res = await axios.get(`${BASE_URL}/check`, {
    withCredentials: true,
  });
  return res.data;
};
