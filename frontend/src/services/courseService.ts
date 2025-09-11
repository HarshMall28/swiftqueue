import axios from "axios";
import type { Course } from "../types/course"; // your Course interface

const BASE_URL = "http://localhost:8000/routes";

export const fetchCourses = async (): Promise<Course[]> => {
  const response = await axios.get(`${BASE_URL}/get.php`);
  return response.data;
};

export const createCourse = async (data: Omit<Course, "id">) => {
  const response = await axios.post(`${BASE_URL}/create.php`, data);
  return response.data;
};

export const updateCourse = async (
  id: number,
  data: Omit<Course, "id">
) => {
  const response = await axios.put(
    `${BASE_URL}/update.php?id=${id}`,
    data
  );
  return response.data;
};

export const deleteCourse = async (id: number) => {
  const response = await axios.delete(
    `${BASE_URL}/delete.php?id=${id}`
  );
  return response.data;
};
