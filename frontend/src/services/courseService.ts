import axios from "axios";
import type { Course } from "../types/course";

const BASE_URL = "http://localhost:8000";

export const fetchCourses = async (): Promise<Course[]> => {
  const response = await axios.get(`${BASE_URL}/courses`, {
    withCredentials: true,
  });
  return response.data;
};

export const createCourse = async (data: Omit<Course, "id">) => {
  const response = await axios.post(`${BASE_URL}/courses`, data, {
    withCredentials: true,
  });
  return response.data;
};

export const updateCourse = async (
  id: number,
  data: Omit<Course, "id">
) => {
  const response = await axios.put(
    `${BASE_URL}/courses/${id}`,
    data,
    {
      withCredentials: true,
    }
  );
  return response.data;
};

export const deleteCourse = async (id: number) => {
  const response = await axios.delete(`${BASE_URL}/courses/${id}`, {
    withCredentials: true,
  });
  return response.data;
};
