import type { Course } from "../types/course";

export const mockCourses: Course[] = [
  {
    id: 1,
    name: "Advanced React",
    status: "active",
    start_datetime: "2025-10-01 09:00:00",
    end_datetime: "2025-12-01 11:00:00",
  },
  {
    id: 2,
    name: "Data Structures in JS",
    status: "inactive",
    start_datetime: "2025-07-01 09:00:00",
    end_datetime: "2025-08-15 11:00:00",
  },
  {
    id: 3,
    name: "TypeScript Mastery",
    status: "active",
    start_datetime: "2025-09-10 10:00:00",
    end_datetime: "2025-11-10 12:00:00",
  },
  {
    id: 4,
    name: "UI/UX for Developers",
    status: "active",
    start_datetime: "2025-08-05 09:00:00",
    end_datetime: "2025-10-05 11:00:00",
  },
];
