export type CourseStatus = "active" | "inactive";

export interface Course {
  id: number;
  name: string;
  status: CourseStatus;
  start_datetime: string;
  end_datetime: string;
}
