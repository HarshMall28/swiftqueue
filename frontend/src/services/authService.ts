import axios from "axios";

const BASE_URL = "http://localhost:8000/routes/user";

export const loginUser = async (email: string, password: string) => {
  const res = await axios.post(
    `${BASE_URL}/login.php`,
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
    `${BASE_URL}/register.php`,
    { name, email, password },
    { withCredentials: true }
  );
  return res.data;
};

export const logoutUser = async () => {
  const res = await axios.post(
    `${BASE_URL}/logout.php`,
    {},
    { withCredentials: true }
  );
  return res.data;
};

export const checkAuth = async () => {
  const res = await axios.get(`${BASE_URL}/check.php`, {
    withCredentials: true,
  });
  return res.data;
};
